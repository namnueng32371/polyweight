@extends('home.main')
@section('title', 'chemicalorder')

@section('content')
    <div class="px-4 pt-6">
        <div class="w-full grid-cols-1 gap-4 full xl:grid-cols-2 2xl:grid-cols-3">
            <div class="p-4 bg-white rounded-lg shadow sm:p-6 xl:p-6 2xl:col-span-2">

                {{-- Breadcrumb --}}
                <div class="flex items-center justify-between mt-2">
                    <h3 class="text-xl font-bold leading-none text-gray-900">ใบสั่งเตรียมสารเคมี</h3>
                    <ol class="inline-flex items-center p-2 text-sm font-medium rounded-lg">
                        <li class="flex items-center">
                            <a href="{{ route('dashboard.index') }}"
                                class="inline-flex items-center p-2 text-sm font-medium rounded-lg hover:text-blue-500">
                                <i class="bi bi-house-door-fill"></i></a><span class="mx-2">/</span>
                        </li>
                        <li class="flex items-center">
                            <p class="text-gray-600 transition-colors duration-300">ใบสั่งเตรียมสารเคมี</p>
                        </li>
                    </ol>
                </div>
                <hr>
                {{-- End Breadcrumb --}}

                <div class="relative flex flex-col w-full min-w-0 mb-0 break-words">
                    <div class="px-4 pb-0 mb-0 ">
                        <div class="flex-auto px-4 pt-4 lg:px-4">
                            {{-- Form Order Chemical --}}
                            <form>
                                <div class="flex flex-wrap">

                                    <div class="w-full px-3 lg:w-4/12">
                                        <div class="relative w-full mb-3">
                                            <label class="block mb-2 font-bold uppercase text-l text-blueGray-600">
                                                เลขที่ใบสั่งเตรียมสารเคมี
                                            </label>
                                            <input name="order_number"
                                                class="w-full px-4 py-6 transition-all duration-150 ease-linear bg-white border-0 rounded shadow text-xl placeholder-blueGray-300 text-blueGray-600 focus:outline-none focus:ring"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="w-full px-3 lg:w-4/12">
                                        <div class="relative w-full mb-3">
                                            <label class="block mb-2 font-bold uppercase text-l text-blueGray-600">
                                                วันที่
                                            </label>
                                            <input name="order_date"
                                                class="w-full px-4 py-6 transition-all duration-150 ease-linear bg-white border-0 rounded shadow text-xl placeholder-blueGray-300 text-blueGray-600 focus:outline-none focus:ring"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="w-full px-3 lg:w-4/12">
                                        <div class="relative w-full mb-3">
                                            <label class="block mb-2 font-bold uppercase text-l text-blueGray-600">
                                                ผู้เตรียมสารเคมี
                                            </label>
                                            <input type="text" name="prepared_by"
                                                class="w-full px-4 py-6 transition-all duration-150 ease-linear bg-white border-0 rounded shadow text-xl placeholder-blueGray-300 text-blueGray-600 focus:outline-none focus:ring"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="w-full px-3 lg:w-4/12">
                                        <div class="relative w-full mb-3">
                                            <label class="block mb-2 font-bold uppercase text-l text-blueGray-600">
                                                สารเคมี
                                            </label>
                                            <input type="text" name="chemical_name"
                                                class="w-full px-4 py-6 transition-all duration-150 ease-linear bg-white border-0 rounded shadow text-xl placeholder-blueGray-300 text-blueGray-600 focus:outline-none focus:ring"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="w-full px-4 lg:w-4/12">
                                        <div class="relative w-full mb-3">
                                            <label class="block mb-2 font-bold uppercase text-l text-blueGray-600">
                                                จำนวนสูตร
                                            </label>
                                            <input type="number" name="quantity"
                                                class="w-full px-4 py-6 transition-all duration-150 ease-linear bg-white border-0 rounded shadow text-xl placeholder-blueGray-300 text-blueGray-600 focus:outline-none focus:ring"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="w-full px-4 lg:w-4/12">
                                        <div class="relative w-full mb-3">
                                            <label class="block mb-2 font-bold uppercase text-l text-blueGray-600">
                                                เวลาแผนที่กำหนด
                                            </label>
                                            <input name="plan_time"
                                                class="w-full px-4 py-6 transition-all duration-150 ease-linear bg-white border-0 rounded shadow text-xl placeholder-blueGray-300 text-blueGray-600 focus:outline-none focus:ring"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="w-full px-4 lg:w-4/12">
                                        <div class="relative w-full mb-3">
                                            <label class="block mb-2 font-bold uppercase text-l text-blueGray-600">
                                                เวลาแผนที่เริ่มต้น
                                            </label>
                                            <input name="plan_start"
                                                class="w-full px-4 py-6 transition-all duration-150 ease-linear bg-white border-0 rounded shadow text-xl placeholder-blueGray-300 text-blueGray-600 focus:outline-none focus:ring"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="w-full px-4 lg:w-4/12">
                                        <div class="relative w-full mb-3">
                                            <label class="block mb-2 font-bold uppercase text-l text-blueGray-600">
                                                เวลาที่เริ่มต้นจริง
                                            </label>
                                            <input name="actualstart-chemicalorder"
                                                class="w-full px-4 py-6 transition-all duration-150 ease-linear bg-white border-0 rounded shadow text-xl placeholder-blueGray-300 text-blueGray-600 focus:outline-none focus:ring"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="w-full px-4 lg:w-4/12">
                                        <div class="relative w-full mb-3">
                                            <label class="block mb-2 font-bold uppercase text-l text-blueGray-600">
                                                เวลาที่หยุดจริง
                                            </label>
                                            <input name="actualstop-chemicalorder"
                                                class="w-full px-4 py-6 transition-all duration-150 ease-linear bg-white border-0 rounded shadow text-xl placeholder-blueGray-300 text-blueGray-600 focus:outline-none focus:ring"
                                                readonly>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            {{-- End Form Order Chemical --}}

                            {{-- Button --}}
                            <div class="px-4 py-4 bg-white">
                                <!-- ปุ่ม Confirm สารเคมี -->
                                <button id="btn-confirm-chemical"
                                    class="inline-flex items-center px-4 py-6 m-1 text-base font-medium text-white bg-yellow-500 rounded-md hover:bg-yellow-600 focus:ring-2 focus:ring-yellow-300 focus:outline-none">
                                    <i class="w-5 h-6 mr-2 bi bi-file-earmark-text"></i>
                                    Confirm ใบสั่งเตรียมสารเคมี
                                </button>

                                <!-- ปุ่ม สแกน Barcode บัตรพนักงาน -->
                                <button id="btn-scan-barcode"
                                    class="inline-flex items-center px-4 py-6 m-1 text-base font-medium text-white bg-blue-500 rounded-md cursor-not-allowed disabled:opacity-50"
                                    disabled>
                                    <i class="w-5 h-6 mr-2 bi bi-file-earmark-text"></i>
                                    สแกน Barcode บัตรพนักงาน
                                </button>

                                <!-- ปุ่ม เริ่มชั่ง -->
                                <button id="btn-start-weighing"
                                    class="inline-flex items-center px-4 py-6 m-1 text-base font-medium text-white bg-green-500 rounded-md cursor-not-allowed disabled:opacity-50"
                                    disabled>
                                    <i class="w-5 h-6 mr-2 bi bi-play-fill"></i>
                                    เริ่มชั่ง
                                </button>

                                <!-- ปุ่ม หยุด -->
                                <button id="btn-stop-weighing"
                                    class="inline-flex items-center px-4 py-6 m-1 text-base font-medium text-white bg-red-500 rounded-md cursor-not-allowed disabled:opacity-50"
                                    disabled>
                                    <i class="w-5 h-6 mr-2 bi bi-x-circle"></i>
                                    หยุด
                                </button>
                            </div>
                            {{-- End Button --}}

                            <!-- Popup -->
                            <div id="popup-scan"
                                class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black/50">
                                <div class="p-10 bg-white rounded shadow-lg w-[500px] h-[300px]">
                                    <p class="mb-6 text-xl font-medium text-gray-800">กรุณาสแกน Barcode Confirm สารเคมี</p>
                                    <!-- ช่อง Input -->
                                    <input id="input-barcode" type="text" placeholder="กรอกข้อมูล Barcode"
                                        class="w-full px-4 py-6 mb-6 text-lg border rounded-md focus:outline-none focus:ring focus:ring-blue-300" />
                                    <div class="flex justify-end">
                                        <button id="btn-close-popup"
                                        class="px-8 py-4 text-white bg-blue-500 rounded hover:bg-blue-600">ปิด</button>
                                    </div>
                                </div>
                            </div>

                            <div id="popup-employee-scan"
                                class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black/50">
                                <div class="p-10 bg-white rounded shadow-lg w-[500px] h-[300px]">
                                    <p class="mb-6 text-xl font-medium text-gray-800">กรุณาสแกนบัตรพนักงาน</p>
                                    <!-- Input สำหรับการกรอกข้อมูลเพิ่มเติม -->
                                    <input type="text" id="employee-id" placeholder="กรอก Employee ID" 
                                        class="w-full px-4 py-6 mb-6 text-lg border rounded">
                                    <div class="flex justify-end">
                                    <button id="btn-close-employee-popup"
                                        class="px-8 py-4 text-white bg-blue-500 rounded hover:bg-blue-600">ปิด</button>
                                    </div>
                                </div>
                            </div>

                            <div id="barcode-scan-chemical"
                                class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black/50">
                                <div class="p-10 bg-white rounded-lg shadow-lg w-[500px] h-[300px]">
                                    <p class="mb-6 text-xl font-medium text-gray-800">สแกน Barcode เพื่อยืนยันสารเคมี</p>
                                    <!-- Scan Barcode ยืนยันสารเคมี -->
                                    <input type="text" id="barcode-input" placeholder="สแกน Barcode สารเคมี"
                                        class="w-full px-4 py-6 mb-6 border border-gray-300 rounded" />
                                    <div class="flex justify-end">
                                        <button id="cancel-barcode"
                                            class="px-8 py-4 text-white bg-blue-500 rounded hover:bg-blue-600">ปิด</button>
                                    </div>
                                </div>
                            </div>

                            {{-- ทดสอบหน้านี้หนักๆ --}}
                            {{-- popup Start --}}
                            <div id="popup-weight-details" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black/50">
                                <div class="p-6 bg-white rounded-lg shadow-lg">
                                    <h2 class="mb-4 text-xl font-bold">Weight Details</h2>
                                    <div class="mb-4">
                                        <div class="text-lg">Weight</div>
                                        <div id="weight-value" class="text-3xl text-green-600">0.00</div>
                                    </div>
                                    <div class="mb-4">
                                        <div class="text-lg">Control</div>
                                        <div>
                                            <label for="min-value" class="block text-sm">Min:</label>
                                            <div id="min" class="text-3xl text-green-600">0.00</div>
                                            <label for="max-value" class="block text-sm">Max:</label>
                                            <div id="max" class="text-3xl text-green-600">0.00</div>
                                        </div>
                                    </div>
                                    <button id="close-weight-popup"
                                        class="px-4 py-2 mt-4 text-white bg-red-500 rounded-lg">ปิด</button>
                                            </div>
                                        </div>

                                        <!-- Popup Notification -->
                                        <div id="notification-popup"
                                            class="fixed z-50 hidden p-4 bg-white border rounded shadow-lg bottom-4 right-4">
                                            <div class="flex items-center justify-between">
                                                <p id="notification-message" class="text-base text-gray-800"></p>
                                                <button id="btn-close-notification" class="ml-4 text-gray-500 hover:text-red-600">
                                                    <i class="bi bi-x"></i>
                                                </button>
                                            </div>
                                        </div>
                                        {{-- END POPUP --}}
                                    </div>
                                </div>
                            </div>
            </div>

            {{-- Section Table --}}
            <div class="p-4 mt-4 bg-white rounded-lg shadow sm:p-6 xl:p-8 2xl:col-span-2">

                {{-- Table --}}
                <div class="max-w-full mx-auto mt-4">
                    <div
                        class="relative flex flex-col w-full h-full bg-white shadow-md text-slate-700 rounded-xl bg-clip-border">

                        <div
                            class="relative mx-4 mt-4 overflow-hidden bg-white rounded-none text-slate-700 bg-clip-border">
                            <div class="flex items-center justify-between ">
                                <div>
                                    <h3 class="text-lg font-semibold text-slate-800"></h3>
                                    <strong class="text-slate-500">ตารางรายการชั่ง</strong>
                                </div>
                                <div class="flex flex-col gap-2 shrink-0 sm:flex-row">
                                </div>
                            </div>
                        </div>

                        {{-- Head Table --}}
                        <div class="p-0 overflow-scroll">
                            <table id="chemical-table" class="w-full mt-4 text-left table-auto min-w-max">
                                <thead>
                                    <tr>
                                        <th
                                            class="p-4 transition-colors cursor-pointer border-y border-slate-200 bg-slate-50 hover:bg-slate-100">
                                            <p
                                                class="flex items-center justify-between gap-2 font-sans text-base font-normal leading-none text-slate-500">
                                                No.
                                                <i class="text-base bi bi-chevron-expand"></i>
                                            </p>
                                        </th>
                                        <th
                                            class="p-4 transition-colors cursor-pointer border-y border-slate-200 bg-slate-50 hover:bg-slate-100">
                                            <p
                                                class="flex items-center justify-between gap-2 font-sans text-base font-normal leading-none text-slate-500">
                                                รหัสสูตร
                                                <i class="text-base bi bi-chevron-expand"></i>
                                            </p>
                                        </th>
                                        <th
                                            class="p-4 transition-colors cursor-pointer border-y border-slate-200 bg-slate-50 hover:bg-slate-100">
                                            <p
                                                class="flex items-center justify-between gap-2 font-sans text-base font-normal leading-none text-slate-500">
                                                CLN.
                                                <i class="text-base bi bi-chevron-expand"></i>
                                            </p>
                                        </th>
                                        <th
                                            class="p-4 transition-colors cursor-pointer border-y border-slate-200 bg-slate-50 hover:bg-slate-100">
                                            <p
                                                class="flex items-center justify-between gap-2 font-sans text-base font-normal leading-none text-slate-500">
                                                ช่องที่
                                                <i class="text-base bi bi-chevron-expand"></i>
                                            </p>
                                        </th>
                                        <th
                                            class="p-4 transition-colors cursor-pointer border-y border-slate-200 bg-slate-50 hover:bg-slate-100">
                                            <p
                                                class="flex items-center justify-between gap-2 font-sans text-base font-normal leading-none text-slate-500">
                                                Batch
                                                <i class="text-base bi bi-chevron-expand"></i>
                                            </p>
                                        </th>
                                        <th
                                            class="p-4 transition-colors cursor-pointer border-y border-slate-200 bg-slate-50 hover:bg-slate-100">
                                            <p
                                                class="flex items-center justify-between gap-2 font-sans text-base font-normal leading-none text-slate-500">
                                                Min
                                                <i class="text-base bi bi-chevron-expand"></i>
                                            </p>
                                        </th>
                                        <th
                                            class="p-4 transition-colors cursor-pointer border-y border-slate-200 bg-slate-50 hover:bg-slate-100">
                                            <p
                                                class="flex items-center justify-between gap-2 font-sans text-base font-normal leading-none text-slate-500">
                                                Mean
                                                <i class="text-base bi bi-chevron-expand"></i>
                                            </p>
                                        </th>
                                        <th
                                            class="p-4 transition-colors cursor-pointer border-y border-slate-200 bg-slate-50 hover:bg-slate-100">
                                            <p
                                                class="flex items-center justify-between gap-2 font-sans text-base font-normal leading-none text-slate-500">
                                                Max
                                                <i class="text-base bi bi-chevron-expand"></i>
                                            </p>
                                        </th>
                                        <th
                                            class="p-4 transition-colors cursor-pointer border-y border-slate-200 bg-slate-50 hover:bg-slate-100">
                                            <p
                                                class="flex items-center justify-between gap-2 font-sans text-base font-normal leading-none text-slate-500">
                                                Std.Time
                                                <i class="text-base bi bi-chevron-expand"></i>
                                            </p>
                                        </th>
                                        <th
                                            class="p-4 transition-colors cursor-pointer border-y border-slate-200 bg-slate-50 hover:bg-slate-100">
                                            <p
                                                class="flex items-center justify-between gap-2 font-sans text-base font-normal leading-none text-slate-500">
                                                Start
                                                <i class="text-base bi bi-chevron-expand"></i>
                                            </p>
                                        </th>
                                        <th
                                            class="p-4 transition-colors cursor-pointer border-y border-slate-200 bg-slate-50 hover:bg-slate-100">
                                            <p
                                                class="flex items-center justify-between gap-2 font-sans text-base font-normal leading-none text-slate-500">
                                                End
                                                <i class="text-base bi bi-chevron-expand"></i>
                                            </p>
                                        </th>
                                        <!-- <th
                                            class="p-4 transition-colors cursor-pointer border-y border-slate-200 bg-slate-50 hover:bg-slate-100">
                                            <p
                                                class="flex items-center justify-between gap-2 font-sans text-base font-normal leading-none text-slate-500">
                                                Action
                                                <i class="text-base bi bi-chevron-expand"></i>
                                            </p>
                                        </th> -->
                                    </tr>
                                </thead>
                                <tbody id="chemical-tbody" name="chemical-tbody">
                                    <!-- รายการจะถูกเพิ่มที่นี่ -->

                                </tbody>
                            </table>
                        </div>
                        {{-- End Head Table --}}

                        {{-- ปุ่ม Pagination --}}
                        <div class="flex items-center justify-between p-3">
                            <p class="block text-base text-slate-500">
                                <span id="pagination-showing">Showing to {{ $chemicallists->lastItem() }} of
                                    {{ $chemicallists->total() }} entries</span>
                            </p>
                            <div class="flex gap-1">
                                {{-- ปุ่ม Previous --}}
                                <button id="pagination-previous"
                                    class="rounded border border-slate-300 py-2.5 px-3 text-center text-base font-semibold text-slate-600 transition-all hover:opacity-75 focus:ring focus:ring-slate-300 {{ $chemicallists->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}"
                                    {{ $chemicallists->onFirstPage() ? 'disabled' : '' }}>
                                    Previous
                                </button>

                                {{-- ปุ่ม Next --}}
                                <button id="pagination-next"
                                    class="rounded border border-slate-300 py-2.5 px-3 text-center text-base font-semibold text-slate-600 transition-all hover:opacity-75 focus:ring focus:ring-slate-300 {{ !$chemicallists->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}"
                                    {{ !$chemicallists->hasMorePages() ? 'disabled' : '' }}>
                                    Next
                                </button>
                            </div>
                        </div>
                        {{-- End Pagination --}}
                    </div>
                </div>
                {{-- End Table --}}
            </div>
            {{-- End Section Table --}}

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
    function fetchWeight() {
        $.get('/api/weights/latest')
            .done(function (data) {
                if (data && data.value) {
                    $('#weight-value').text(
                        parseFloat(data.value).toFixed(2)
                    );
                }
            })
            .fail(function (err) {
                console.error('Fetch weight error', err);
            });
    }
    setInterval(fetchWeight, 1000);
    fetchWeight();
    </script>

    <script>
    // สมมติว่าคุณเรียก API checkChemical ด้วย AJAX
    fetch('/check-chemical', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ barcode: 'TMQ' }) // barcode ที่คุณสแกน
    })
    .then(response => response.json())
    .then(data => {
        if (data.exists) {
            // แสดงค่า min และ max ใน div
            document.getElementById('min').innerText = data.min;
            document.getElementById('max').innerText = data.max;
        } else {
            alert(data.message);
        }
    })
    .catch(error => console.error('Error:', error));
    </script>

@endsection
