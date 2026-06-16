// ดึง Element ต่างๆ
const btnConfirmChemical = document.getElementById("btn-confirm-chemical");
const btnScanBarcode = document.getElementById("btn-scan-barcode");
const btnStartWeighing = document.getElementById("btn-start-weighing");
const btnStopWeighing = document.getElementById("btn-stop-weighing");
const popupScan = document.getElementById("popup-scan");
const btnClosePopup = document.getElementById("btn-close-popup");
const inputBarcode = document.getElementById("input-barcode");
const popupEmployeeScan = document.getElementById("popup-employee-scan");
const btnCloseEmployeePopup = document.getElementById(
    "btn-close-employee-popup",
);
const chemicalTbody = document.getElementById("chemical-tbody");

// ดึง Element ของ Notification Popup
const notificationPopup = document.getElementById("notification-popup");
const notificationMessage = document.getElementById("notification-message");
const btnCloseNotification = document.getElementById("btn-close-notification");

// ดึง input ของ Popup สแกนบัตรพนักงาน
const employeeIdInput = document.getElementById("employee-id");

// ดึง Element ของ Popup การชั่งน้ำหนัก
const popupWeightDetails = document.getElementById("popup-weight-details");
const btnCloseWeightPopup = document.getElementById("close-weight-popup");

// ปรับสีของปุ่ม
btnConfirmChemical.classList.add(
    "bg-yellow-500",
    "text-white",
    "hover:bg-yellow-600",
    "focus:ring-2",
    "focus:ring-yellow-300",
);
btnScanBarcode.classList.add(
    "bg-blue-500",
    "text-white",
    "hover:bg-blue-600",
    "focus:ring-2",
    "focus:ring-blue-300",
);
btnStartWeighing.classList.add(
    "bg-green-500",
    "text-white",
    "hover:bg-green-600",
    "focus:ring-2",
    "focus:ring-green-300",
);
btnStopWeighing.classList.add(
    "bg-red-500",
    "text-white",
    "hover:bg-red-600",
    "focus:ring-2",
    "focus:ring-red-300",
);

// Event: เมื่อคลิกปุ่ม Confirm สารเคมี
btnConfirmChemical.addEventListener("click", () => {
    // แสดง Popup สำหรับการสแกน
    popupScan.classList.remove("hidden");

    // ตั้ง focus ที่ช่อง input
    setTimeout(() => {
        inputBarcode.focus();
    }, 100);

    // ปิดปุ่ม "Confirm สารเคมี" หลังจากกดแล้ว
    btnConfirmChemical.disabled = true;
    btnConfirmChemical.classList.add("cursor-not-allowed", "bg-gray-300");
    btnConfirmChemical.classList.remove("bg-yellow-500", "hover:bg-yellow-600");

    // ปิดปุ่ม "สแกน Barcode บัตรพนักงาน" เพื่อป้องกันการข้ามขั้นตอน
    btnScanBarcode.disabled = true;
    btnScanBarcode.classList.add("cursor-not-allowed", "bg-gray-300");
    btnScanBarcode.classList.remove("bg-blue-500", "hover:bg-blue-600");
});

// Event: เมื่อกด Enter ในช่อง Input
inputBarcode.addEventListener("keydown", async (event) => {
    if (event.key === "Enter") {
        const barcode = inputBarcode.value.trim();

        if (barcode) {
            try {
                const response = await fetch("/check-barcode", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector(
                            'meta[name="csrf-token"]',
                        ).content,
                    },
                    body: JSON.stringify({ barcode }),
                });

                if (!response.ok) {
                    throw new Error(
                        "เกิดข้อผิดพลาดในการเชื่อมต่อกับเซิร์ฟเวอร์",
                    );
                }

                const data = await response.json();

                if (data.exists && data.chemical) {
                    const chemical = data.chemical;

                    // เติมข้อมูลลงในกรอบสีแดงที่ 1 (ข้อมูลใบสั่งเตรียมสารเคมี)
                    document.querySelector("input[name='order_number']").value =
                        chemical.code;
                    document.querySelector("input[name='order_date']").value =
                        chemical.date;
                    document.querySelector("input[name='prepared_by']").value =
                        chemical.prepared_by;
                    document.querySelector(
                        "input[name='chemical_name']",
                    ).value = chemical.name;
                    document.querySelector("input[name='quantity']").value =
                        chemical.quantity;
                    document.querySelector("input[name='plan_time']").value =
                        chemical.plan_time;
                    document.querySelector("input[name='plan_start']").value =
                        chemical.plan_start;

                    // // เติมข้อมูลในกรอบสีแดงที่ 2 (ตารางรายการชั่ง)
                    const chemicalTbody =
                        document.getElementById("chemical-tbody");
                    chemicalTbody.innerHTML = ""; // ล้างข้อมูลเก่าก่อน

                    if (data.chemicalLists && data.chemicalLists.length > 0) {
                        data.chemicalLists.forEach((list, index) => {
                            const newRow = chemicalTbody.insertRow(-1);
                            newRow.innerHTML = `
                                <td>${index + 1}</td>
                                <td>${list.code}</td>
                                <td>${list.cln}</td>
                                <td>${list.channel}</td>
                                <td>${list.batch}</td>
                                <td>${list.min}</td>
                                <td>${list.mean}</td>
                                <td>${list.max}</td>
                                <td>${list.std_time || "-"}</td>
                                <td>${list.start || "-"}</td>
                                <td>${list.end || "-"}</td>
                            `;
                        });
                    }

                    // แสดง Notification ✅
                    showNotification("✅ Confirm ถังสารเคมีถูกต้อง", 3000);

                    // ปิด Popup
                    popupScan.classList.add("hidden");

                    // เปิดปุ่ม "สแกน Barcode บัตรพนักงาน" หลังจากยืนยันแล้ว
                    btnScanBarcode.disabled = false;
                    btnScanBarcode.classList.remove(
                        "cursor-not-allowed",
                        "bg-gray-300",
                    );
                    btnScanBarcode.classList.add(
                        "bg-blue-500",
                        "hover:bg-blue-600",
                    );
                } else {
                    showNotification("❌ ไม่พบถังสารเคมีนี้อยู่ในระบบ", 3000);

                    inputBarcode.value = ""; // ล้างข้อมูลใน input
                    inputBarcode.focus();
                }
            } catch (error) {
                console.error("เกิดข้อผิดพลาดในการตรวจสอบข้อมูล:", error);
                showNotification(
                    "⚠️ เกิดข้อผิดพลาดในการตรวจสอบข้อมูล กรุณาลองใหม่อีกครั้ง",
                    3000,
                );
            }
        } else {
            // ถ้าช่องว่างให้แจ้งเตือนและ focus กลับไปที่ input
            showNotification("⚠️ กรุณาสแกน Barcode ถังสารเคมี", 3000);
            inputBarcode.focus();
        }
    }
});

// Event: เมื่อกดปุ่มปิดใน Popup
btnClosePopup.addEventListener("click", () => {
    // ปิด Popup
    popupScan.classList.add("hidden");

    // เปิดปุ่ม "Confirm สารเคมี" อีกครั้ง
    btnConfirmChemical.disabled = false;
    btnConfirmChemical.classList.remove("cursor-not-allowed", "bg-gray-300");
    btnConfirmChemical.classList.add("bg-yellow-500", "hover:bg-yellow-600");
});

// Event: เมื่อคลิกปุ่ม "สแกนบัตรพนักงาน"
btnScanBarcode.addEventListener("click", () => {
    // แสดง Popup สำหรับการสแกนบัตรพนักงาน
    popupEmployeeScan.classList.remove("hidden");
});

// Event: เมื่อคลิกปุ่มปิดใน Popup การสแกนบัตรพนักงาน
btnCloseEmployeePopup.addEventListener("click", () => {
    // เก็บค่าที่กรอกใน input ของพนักงาน
    const employeeId = employeeIdInput.value.trim();

    if (employeeId) {
        console.log("Employee ID:", employeeId); // ทำอะไรกับข้อมูลนี้ได้ตามต้องการ
    }

    // ปิด Popup การสแกนบัตรพนักงาน
    popupEmployeeScan.classList.add("hidden");
});

// Event: เมื่อคลิกปุ่ม "หยุดการชั่งน้ำหนัก"
btnStopWeighing.addEventListener("click", () => {
    // แสดง Notification แจ้งเตือน
    showNotification("❌ หยุดการชั่งน้ำหนักแล้ว", 3000);

    // ปิดปุ่ม "เริ่ม" (btnStartWeighing)
    btnStartWeighing.disabled = true;
    btnStartWeighing.classList.add("cursor-not-allowed", "bg-gray-300");
    btnStartWeighing.classList.remove("bg-green-500", "hover:bg-green-600");

    // เปิดปุ่ม "สแกนบัตรพนักงาน" เพื่อให้สามารถเริ่มกระบวนการใหม่
    btnScanBarcode.disabled = false;
    btnScanBarcode.classList.remove("cursor-not-allowed", "bg-gray-300");
    btnScanBarcode.classList.add("bg-blue-500", "hover:bg-blue-600");
});

// Event: เมื่อคลิกปุ่ม "เริ่ม"
btnStartWeighing.addEventListener("click", () => {
    const barcodeScanPopup = document.getElementById("barcode-scan-chemical");
    barcodeScanPopup.classList.remove("hidden");

    // โฟกัสไปที่ช่องสแกน Barcode ทันที
    document.getElementById("barcode-input").focus();

    // ปิดปุ่ม "เริ่ม" และเปิดปุ่ม "หยุด"
    btnStartWeighing.disabled = true;
    btnStartWeighing.classList.add("cursor-not-allowed", "bg-gray-300");
    btnStartWeighing.classList.remove("bg-green-500", "hover:bg-green-600");

    btnStopWeighing.disabled = false;
    btnStopWeighing.classList.remove("cursor-not-allowed", "bg-gray-300");
    btnStopWeighing.classList.add("bg-red-500", "hover:bg-red-600");
});

// Event: เมื่อกดปุ่มในช่องสแกน Barcode ยืนยันสารเคมีก่อน เริ่ม
document
    .getElementById("barcode-input")
    .addEventListener("keypress", async (e) => {
        if (e.key === "Enter") {
            const barcodeInput = document
                .getElementById("barcode-input")
                .value.trim();

            if (barcodeInput) {
                try {
                    // ส่งข้อมูลไปตรวจสอบที่เซิร์ฟเวอร์
                    const response = await fetch("/check-chemical", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document.querySelector(
                                'meta[name="csrf-token"]',
                            ).content, // สำหรับ Laravel
                        },
                        body: JSON.stringify({ barcode: barcodeInput }),
                    });

                    const data = await response.json();

                    if (data.exists) {
                        // ถ้าชื่อสารเคมีมีอยู่ในฐานข้อมูล
                        console.log("ชื่อสารเคมีที่สแกน:", data.chemical_name);

                        // แจ้งเตือนว่ายืนยันสำเร็จ
                        showNotification("✅ ยืนยันสารเคมีถูกต้อง");

                        // ปิด Popup สแกน
                        document
                            .getElementById("barcode-scan-chemical")
                            .classList.add("hidden");

                        // แสดง Popup ชั่งน้ำหนัก
                        popupWeightDetails.classList.remove("hidden");

                        // เคลียร์ช่องสแกน
                        document.getElementById("barcode-input").value = "";
                    } else {
                        // ถ้าชื่อสารเคมีไม่มีในฐานข้อมูล
                        showNotification("❌ ชื่อสารเคมีไม่พบในฐานข้อมูล");
                    }
                } catch (error) {
                    console.error(
                        "⚠️ เกิดข้อผิดพลาดในการตรวจสอบชื่อสารเคมี:",
                        error,
                    );
                    showNotification(
                        "⚠️ เกิดข้อผิดพลาดในการตรวจสอบชื่อสารเคมี",
                    );
                }
            } else {
                showNotification("⚠️ กรุณาสแกน Barcode เพื่อยืนยันสารเคมีก่อน");
            }
        }
    });

// Event: เมื่อคลิกปุ่ม "ปิด"
document.getElementById("cancel-barcode").addEventListener("click", () => {
    document.getElementById("barcode-scan-chemical").classList.add("hidden");

    // รีเซ็ตปุ่ม
    btnStartWeighing.disabled = false;
    btnStartWeighing.classList.remove("cursor-not-allowed", "bg-gray-300");
    btnStartWeighing.classList.add("bg-green-500", "hover:bg-green-600");

    btnStopWeighing.disabled = true;
    btnStopWeighing.classList.add("cursor-not-allowed", "bg-gray-300");
    btnStopWeighing.classList.remove("bg-red-500", "hover:bg-red-600");
});

// Event: เมื่อคลิกปุ่มปิด Popup น้ำหนัก
btnCloseWeightPopup.addEventListener("click", () => {
    // ซ่อน Popup การแสดงน้ำหนัก
    popupWeightDetails.classList.add("hidden");

    // เปิดปุ่ม "เริ่ม" (btnStartWeighing)
    btnStartWeighing.disabled = false;
    btnStartWeighing.classList.remove("cursor-not-allowed", "bg-gray-300");
    btnStartWeighing.classList.add("bg-green-500", "hover:bg-green-600");

    // ปิดปุ่ม "หยุดการชั่งน้ำหนัก"
    btnStopWeighing.disabled = true;
    btnStopWeighing.classList.add("cursor-not-allowed", "bg-gray-300");
    btnStopWeighing.classList.remove("bg-red-500", "hover:bg-red-600");
});

// ฟังก์ชันแสดง Notification
function showNotification(message, duration = 3000) {
    notificationMessage.textContent = message;
    notificationPopup.classList.remove("hidden");

    // ตั้งเวลาให้ปิดอัตโนมัติ
    const timeoutId = setTimeout(() => {
        notificationPopup.classList.add("hidden");
    }, duration);

    // เมื่อคลิกปุ่มปิด ให้ยกเลิกการปิดอัตโนมัติ
    btnCloseNotification.onclick = () => {
        clearTimeout(timeoutId);
        notificationPopup.classList.add("hidden");
    };
}

let currentPage = 1; // เก็บหน้าปัจจุบัน
let perPage = 5; // จำนวนแถวต่อหน้า

// ฟังก์ชันสำหรับดึงข้อมูลตามหน้า
async function fetchChemicalLists(page = 1) {
    const barcode = inputBarcode.value.trim();

    if (barcode) {
        try {
            const response = await fetch(`/check-barcode?page=${page}`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]',
                    ).content,
                },
                body: JSON.stringify({ barcode }),
            });

            if (!response.ok) {
                throw new Error("เกิดข้อผิดพลาดในการเชื่อมต่อกับเซิร์ฟเวอร์");
            }

            const data = await response.json();

            if (data.exists && data.chemical) {
                const chemical = data.chemical;

                // เติมข้อมูลลงในกรอบสีแดงที่ 1 (ข้อมูลใบสั่งเตรียมสารเคมี)
                document.querySelector("input[name='order_number']").value =
                    chemical.code;
                document.querySelector("input[name='order_date']").value =
                    chemical.date;
                document.querySelector("input[name='prepared_by']").value =
                    chemical.prepared_by;
                document.querySelector("input[name='chemical_name']").value =
                    chemical.name;
                document.querySelector("input[name='quantity']").value =
                    chemical.quantity;
                document.querySelector("input[name='plan_time']").value =
                    chemical.plan_time;
                document.querySelector("input[name='plan_start']").value =
                    chemical.plan_start;

                // เติมข้อมูลในกรอบสีแดงที่ 2 (ตารางรายการชั่ง)
                const chemicalTbody = document.getElementById("chemical-tbody");
                chemicalTbody.innerHTML = ""; // ล้างข้อมูลเก่าก่อน

                if (data.chemicalLists && data.chemicalLists.length > 0) {
                    data.chemicalLists.forEach((list, index) => {
                        const newRow = chemicalTbody.insertRow(-1);
                        // คำนวณเลข No. โดยใช้ firstItem จาก Pagination
                        const rowNumber = data.pagination.first_item + index;
                        newRow.innerHTML = `
                            <td>${rowNumber}</td>
                            <td>${list.code}</td>
                            <td>${list.cln}</td>
                            <td>${list.channel}</td>
                            <td>${list.batch}</td>
                            <td>${list.min}</td>
                            <td>${list.mean}</td>
                            <td>${list.max}</td>
                            <td>${list.std_time || "-"}</td>
                            <td>${list.start || "-"}</td>
                            <td>${list.end || "-"}</td>
                        `;
                    });
                }

                // อัปเดต Pagination
                currentPage = data.pagination.current_page;
                totalPages = data.pagination.last_page;

                // คำนวณค่า to สำหรับข้อความ Showing / อัปเดตข้อความ Showing
                const to = Math.min(
                    currentPage * perPage,
                    data.pagination.total,
                );
                document.getElementById("pagination-showing").textContent =
                    `Showing to ${to} of ${data.pagination.total} entries`;

                // อัปเดตสถานะปุ่ม Previous และ Next
                const prevButton = document.getElementById(
                    "pagination-previous",
                );
                const nextButton = document.getElementById("pagination-next");

                if (currentPage === 1) {
                    prevButton.disabled = true;
                    prevButton.classList.add(
                        "opacity-50",
                        "cursor-not-allowed",
                    );
                } else {
                    prevButton.disabled = false;
                    prevButton.classList.remove(
                        "opacity-50",
                        "cursor-not-allowed",
                    );
                }

                if (currentPage === totalPages) {
                    nextButton.disabled = true;
                    nextButton.classList.add(
                        "opacity-50",
                        "cursor-not-allowed",
                    );
                } else {
                    nextButton.disabled = false;
                    nextButton.classList.remove(
                        "opacity-50",
                        "cursor-not-allowed",
                    );
                }

                showNotification("✅ Confirm ถังสารเคมีถูกต้อง", 3000);

                // ปิด Popup
                popupScan.classList.add("hidden");
            } else {
                showNotification("❌ ไม่พบถังสารเคมีนี้อยู่ในระบบ", 3000);
            }
        } catch (error) {
            console.error("เกิดข้อผิดพลาดในการตรวจสอบข้อมูล:", error);
            showNotification(
                "⚠️ เกิดข้อผิดพลาดในการตรวจสอบข้อมูล กรุณาลองใหม่อีกครั้ง",
                3000,
            );
        }
    }
}

// Event: เมื่อคลิกปุ่ม Previous
document.getElementById("pagination-previous").addEventListener("click", () => {
    if (currentPage > 1) {
        fetchChemicalLists(currentPage - 1);
    }
});

// Event: เมื่อคลิกปุ่ม Next
document.getElementById("pagination-next").addEventListener("click", () => {
    if (currentPage < totalPages) {
        fetchChemicalLists(currentPage + 1);
    }
});

// Event: เมื่อกด Enter ในช่อง Input
inputBarcode.addEventListener("keydown", async (event) => {
    if (event.key === "Enter") {
        await fetchChemicalLists(1); // ดึงข้อมูลหน้าแรก
    }
});

//เมนู profile
// document.addEventListener('DOMContentLoaded', function() {
//     const dropdownButton = document.getElementById('dropdownDefault');
//     const dropdownMenu = document.getElementById('dropdown');

//     dropdownButton.addEventListener('click', function() {
//         dropdownMenu.classList.toggle('hidden');  // แสดง/ซ่อนเมนู
//     });
// });

document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("sidebar");
    const toggleSidebarMobile = document.getElementById("toggleSidebarMobile");
    const sidebarBackdrop = document.getElementById("sidebarBackdrop");
    const iconOpen = document.getElementById("toggleSidebarMobileHamburger");
    const iconClose = document.getElementById("toggleSidebarMobileClose");

    if (!sidebar || !toggleSidebarMobile || !sidebarBackdrop) {
        console.error("ไม่พบองค์ประกอบ Sidebar!");
        return;
    }

    function toggleSidebar() {
        sidebar.classList.toggle("hidden");
        sidebarBackdrop.classList.toggle("hidden");
        iconOpen.classList.toggle("hidden");
        iconClose.classList.toggle("hidden");
    }

    toggleSidebarMobile.addEventListener("click", toggleSidebar);
    sidebarBackdrop.addEventListener("click", toggleSidebar);
});

// Event: เมื่อกด Enter ในช่องกรอก Employee ID
employeeIdInput.addEventListener("keydown", async (event) => {
    if (event.key === "Enter") {
        const employeeId = employeeIdInput.value.trim();
        const orderNumber = document
            .querySelector("input[name='order_number']")
            .value.trim(); // ดึง Code ถังสารเคมี

        if (!employeeId) {
            showNotification("⚠️ กรุณาสแกน Barcode บัตรพนักงาน", 3000);
            employeeIdInput.focus();
            return;
        }

        if (!orderNumber) {
            showNotification("⚠️ กรุณาสแกน Barcode ถังสารเคมี", 3000);
            return;
        }

        try {
            // ส่ง Employee ID และ Order Number ไป Backend
            const response = await fetch("/save-prepared-by", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]',
                    ).content,
                },
                body: JSON.stringify({ employeeId, orderNumber }),
            });

            const data = await response.json();

            if (data.success) {
                // อัปเดตช่อง "ผู้เตรียมสารเคมี" ด้วยชื่อที่ Backend คืนมา
                document.querySelector("input[name='prepared_by']").value =
                    data.employeeName;

                // แสดง Notification ✅
                showNotification("✅ บันทึกข้อมูลสำเร็จ", 2000);

                // ปิด Popup สแกนบัตรพนักงาน
                popupEmployeeScan.classList.add("hidden");

                // ปิดการใช้งานปุ่ม "สแกน Barcode บัตรพนักงาน"
                btnScanBarcode.disabled = true;
                btnScanBarcode.classList.add(
                    "cursor-not-allowed",
                    "bg-gray-300",
                );
                btnScanBarcode.classList.remove(
                    "bg-blue-500",
                    "hover:bg-blue-600",
                );

                // เปิดใช้งานปุ่ม "เริ่ม"
                btnStartWeighing.disabled = false;
                btnStartWeighing.classList.remove(
                    "cursor-not-allowed",
                    "bg-gray-300",
                );
                btnStartWeighing.classList.add(
                    "bg-green-500",
                    "hover:bg-green-600",
                );
            } else {
                // หากไม่มีข้อมูลพนักงานในระบบ ❌
                showNotification(`❌ ${data.error}`, 3000);

                // ล้างค่าในช่องกรอก Employee ID และ focus กลับไปที่ช่อง
                employeeIdInput.value = "";
                employeeIdInput.focus();
            }
        } catch (error) {
            console.error("เกิดข้อผิดพลาด:", error);
            showNotification("⚠️ เกิดข้อผิดพลาด กรุณาลองใหม่", 3000);
        }
    }
});

// ปุ่ม Delete พนักงาน
function openDeleteModal(userId, userName) {
    document.getElementById("confirmDeleteMessage").textContent =
        "Are you sure you want to delete " + userName + "?";
    document.getElementById("confirmDeleteButton").onclick = function () {
        document.getElementById("deleteForm-" + userId).submit();
    };
    document.getElementById("confirmDeleteModal").classList.remove("hidden");
}

function closeDeleteModal() {
    document.getElementById("confirmDeleteModal").classList.add("hidden");
}

// Check-employee
// app.post("/check-employee", (req, res) => {
//     const { employeeId } = req.body;

//     // ตรวจสอบ Employee ID ในฐานข้อมูล
//     const query = "SELECT * FROM Users WHERE EmployeeID = ?";
//     db.query(query, [employeeId], (err, results) => {
//         if (err) {
//             return res.status(500).json({ error: "Database error" });
//         }

//         if (results.length > 0) {
//             // ถ้ามี Employee ID ในระบบ
//             res.json({ exists: true, employeeName: results[0].EmployeeName });
//         } else {
//             // ถ้าไม่มี Employee ID ในระบบ
//             res.json({ exists: false });
//         }
//     });
// });

// บันทึก Employee ID ลงในฐานข้อมูล
// app.post("/save-prepared-by", async (req, res) => {
//     const { employeeId, orderNumber } = req.body;

//     if (!employeeId || !orderNumber) {
//         return res
//             .status(400)
//             .json({ error: "กรุณาระบุ Employee ID และ Code ถังสารเคมี" });
//     }

//     try {
//         // ดึงชื่อพนักงานจากตาราง users
//         const [results] = await db
//             .promise()
//             .query("SELECT name FROM users WHERE EmployeeID = ?", [employeeId]);

//         if (results.length === 0) {
//             return res.status(404).json({ error: "ไม่พบพนักงานในระบบ" });
//         }

//         const employeeName = results[0].name; // ได้ชื่อพนักงานมาแล้ว

//         // อัปเดตลงในตาราง chemical_orders
//         const [updateResults] = await db
//             .promise()
//             .query(
//                 "UPDATE chemical_orders SET prepared_by = ? WHERE order_number = ?",
//                 [employeeName, orderNumber],
//             );

//         if (updateResults.affectedRows === 0) {
//             return res
//                 .status(404)
//                 .json({ error: "ไม่พบคำสั่งสารเคมีนี้ในระบบ" });
//         }

//         res.json({ success: true, employeeName });
//     } catch (err) {
//         console.error("Database error:", err);
//         res.status(500).json({
//             error: "เกิดข้อผิดพลาดในการดึงข้อมูลพนักงานหรืออัปเดตฐานข้อมูล",
//         });
//     }
// });

// สร้างบัตรพนักงาน Barcode
function showEmployeeCard(id, name, employeeID) {
    document.getElementById("employeeName").innerText = name;
    document.getElementById("employeeID").innerText =
        "Employee ID: " + employeeID;

    // ตรวจสอบรหัสพนักงานแล้วโหลดรูปภาพจาก profile_image
    const profileImageUrl = `/storage/profiles/${employeeID}.jpg`; // เปลี่ยนเส้นทางให้ถูกต้องตาม employee_id

    // เช็คว่าไฟล์รูปภาพมีอยู่หรือไม่
    fetch(profileImageUrl)
        .then((response) => {
            if (response.ok) {
                document.getElementById("employeePhoto").src = profileImageUrl;
            } else {
                document.getElementById("employeePhoto").src =
                    "/path/to/default/image.jpg"; // ใช้ภาพเริ่มต้นถ้าไม่พบไฟล์
            }
        })
        .catch((error) => {
            console.error("Error loading image:", error);
            document.getElementById("employeePhoto").src =
                "/path/to/default/image.jpg"; // ใช้ภาพเริ่มต้นถ้าเกิดข้อผิดพลาด
        });

    JsBarcode("#barcode", employeeID, {
        format: "CODE128",
        displayValue: true,
    });

    document.getElementById("employeeCardModal").classList.remove("hidden");
}

function closeModal() {
    document.getElementById("employeeCardModal").classList.add("hidden");
}

function printCard() {
    let employeeID = document
        .getElementById("employeeID")
        .innerText.replace("Employee ID: ", "");
    let employeeName = document.getElementById("employeeName").innerText;
    let employeePhoto = document.getElementById("employeePhoto").src;

    let printWindow = window.open("", "", "width=800,height=600");

    printWindow.document.write(`
        <html>
        <head>
            <title>Print Employee Card</title>
            <!-- เพิ่มสคริปต์ JsBarcode -->
            <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
            <style>
                /* ... CSS เดิม ... */
            </style>
        </head>
        <body>
            <div class="card">
                <img src="${employeePhoto}" alt="Profile Photo" onload="window.initBarcode()">
                <p><strong>${employeeName}</strong></p>
                <p>Employee ID: ${employeeID}</p>
                <svg id="barcodePrint"></svg>
            </div>
            <script>
                // เริ่มสร้างบาร์โค้ดเมื่อรูปภาพโหลดเสร็จ
                window.initBarcode = function() {
                    JsBarcode("#barcodePrint", "${employeeID}", {
                        format: "CODE128",
                        displayValue: true
                    });
                    // พิมพ์ทันทีหลังจากสร้างบาร์โค้ด
                    window.print();
                }
            </script>
        </body>
        </html>
    `);
    printWindow.document.close();
}

// serial port
// const express = require("express");
// const SerialPort = require("serialport");
// const Readline = require("@serialport/parser-readline");
// const app = express();
// const port = 3000;

// let serialPort;
// let latestData = { weight: null, min: null, max: null };

// app.use(express.json());
