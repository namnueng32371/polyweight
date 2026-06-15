@extends('home.main')
@section('title', 'ตั้งค่าการเชื่อมต่อ Serial Port')

@section('content')
    <div class="min-h-screen px-6 py-8 bg-gray-100">
        <div class="max-w-4xl p-8 mx-auto bg-white rounded-lg shadow-lg">
            {{-- Breadcrumb --}}
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-semibold text-gray-900">ตั้งค่าการเชื่อมต่อ Serial Port</h3>
            </div>
            <hr class="mb-6">

            {{-- Content Section --}}
            <div>
                <div class="mb-4">
                    <label for="port-select" class="block mb-2 text-lg font-semibold text-gray-700">เลือกพอร์ต
                        Serial</label>
                    <select id="port-select"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">เลือกพอร์ต...</option>
                        <!-- Port options will be populated here -->
                    </select>
                </div>
                <div class="mb-4">
                    <button id="connect-button"
                        class="w-full px-6 py-2 font-semibold text-white transition bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        เชื่อมต่อ
                    </button>
                </div>
                <div class="mb-4">
                    <button id="refresh-button"
                        class="w-full px-6 py-2 font-semibold text-white transition bg-gray-600 rounded-lg hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        รีเฟรชพอร์ต
                    </button>
                </div>
                <div id="connection-status" class="mb-4">
                    <span class="font-semibold">สถานะ:</span> <span id="status-text">ยังไม่ได้เชื่อมต่อ</span>
                </div>
                <div class="mb-4">
                    <label for="serial-data" class="block mb-2 text-lg font-semibold text-gray-700">ข้อมูลจาก
                        Serial Port</label>
                    <textarea id="serial-data"
                        class="w-full h-48 px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        readonly>
                    </textarea>
                </div>
                <div>
                    <button id="clear-data-button"
                        class="w-full px-6 py-2 font-semibold text-white transition bg-red-600 rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                        ล้างข้อมูล
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            let isConnected = false;
            let currentPort = null;

            // ฟังก์ชันสำหรับแสดงรายการ Port ที่ใช้งานได้
            function populatePorts() {
                $.get('http://localhost:8000/get-ports', function(data) {
                    const ports = data.ports;
                    const portSelect = $('#port-select');
                    portSelect.empty();
                    if (ports.length === 0) {
                        portSelect.append('<option value="">ไม่มีพอร์ต Serial ที่เชื่อมต่อ</option>');
                    } else {
                        ports.forEach(port => {
                            portSelect.append(`<option value="${port}">${port}</option>`);
                        });
                        // Auto select and connect if there's only one port
                        if (ports.length === 1) {
                            portSelect.val(ports[0]);
                            connectPort(ports[0]);
                        }
                    }
                }).fail(function() {
                    alert('ไม่สามารถดึงข้อมูลพอร์ตได้!');
                });
            }

            // ฟังก์ชันสำหรับเชื่อมต่อ Serial Port
            function connectPort(selectedPort) {
                if (selectedPort) {
                    if (isConnected && selectedPort === currentPort) {
                        console.log('พอร์ตนี้ได้เชื่อมต่ออยู่แล้ว');
                        return;
                    }
                    $.post('http://localhost:8000/connect-port', {
                        port: selectedPort
                    }, function(data) {
                        if (data.success) {
                            isConnected = true;
                            currentPort = selectedPort;
                            $('#status-text').text('เชื่อมต่อสำเร็จกับ ' + selectedPort).removeClass('text-red-500')
                                .addClass('text-green-500');
                            getSerialData();
                        } else {
                            isConnected = false;
                            $('#status-text').text('ไม่สามารถเชื่อมต่อได้').removeClass('text-green-500')
                                .addClass('text-red-500');
                            alert('ไม่สามารถเชื่อมต่อได้!');
                        }
                    }).fail(function() {
                        isConnected = false;
                        $('#status-text').text('ไม่สามารถเชื่อมต่อได้').removeClass('text-green-500')
                            .addClass('text-red-500');
                        alert('ไม่สามารถเชื่อมต่อได้!');
                    });
                } else {
                    alert('กรุณาเลือกพอร์ต!');
                }
            }

            $('#connect-button').click(function() {
                const selectedPort = $('#port-select').val();
                connectPort(selectedPort);
            });

            // ฟังก์ชันสำหรับรีเฟรชรายการ Port
            $('#refresh-button').click(function() {
                populatePorts(); // เรียกฟังก์ชัน populatePorts เพื่อรีเฟรชพอร์ต
            });

            // ฟังก์ชันสำหรับดึงข้อมูลจาก Serial Port
            function getSerialData() {
                if (isConnected) {
                    $.get('http://localhost:8000/serial-data', function(data) {
                        const serialData = $('#serial-data');
                        // ตรวจสอบว่า data.data มีค่าหรือไม่ และเป็นตัวเลข
                        if (data.data !== undefined && typeof data.data === 'number') {
                            serialData.val(serialData.val() + data.data + '\n');
                            // Send weight data to chemicalorder page via localStorage
                            localStorage.setItem('weightData', data.data);

                        } else {
                            console.log('ข้อมูลที่ได้รับไม่ถูกต้อง:', data.data);
                        }
                    }).fail(function() {
                        $('#status-text').text('ขาดการเชื่อมต่อ').removeClass('text-green-500').addClass('text-red-500');
                        isConnected = false;
                        alert('ขาดการเชื่อมต่อ');
                    });
                    setTimeout(getSerialData, 100);
                }
            }

            // ฟังก์ชันสำหรับล้างข้อมูลที่แสดง
            $('#clear-data-button').click(function() {
                $('#serial-data').val('');
            });

            // โหลดรายการ Port เมื่อหน้าเว็บโหลดเสร็จ
            populatePorts();
        });
    </script>
@endsection
