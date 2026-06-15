<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Controllers\DashBoardController;
use App\Http\Controllers\ChemicalOrderController;
use App\Http\Controllers\ListChemicalOrderController;
use App\Http\Controllers\AddChemicalOrderController;
use App\Http\Controllers\ConnectPortController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\EditListChemicalOrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\SerialPortController;
use App\Http\Controllers\SerialDataController;
use App\Models\User;
use App\Models\ChemicalOrder;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeightController;

//สร้าง Laravel API
Route::get('/weights', function () {return view('weights');});
//ดึงค่าน้ำหนักไปแสดงในใบสั่งเตรียมสารเคมี

// ทดสอบเปิดเว็บ
Route::get('/', function () {
    return 'Laravel is running!';
});

//ยังไม่เคลียร์
Route::prefix('api')->group(function () {
    Route::post('/serial-data', [SerialPortController::class, 'receiveData']);
    Route::get('/serial-data', [SerialPortController::class, 'getData']);
});

Route::middleware('auth')->group(function () {
    // หน้า Dashboard
    // Route::resource('dashboard', DashBoardController::class);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    // หน้า รายการ chemical order
    Route::resource('chemicalorder', ChemicalOrderController::class);
    // หน้า List chemical order สำหรับอัพโหลดไฟล์
    Route::resource('listchemicalorder', ListChemicalOrderController::class);

    // หน้า connect port
    // ยังไม่เคลียร์
    Route::resource('connectport', ConnectPortController::class);
    // หน้า edit รายการ chemical order
    Route::resource('chemical-orders', EditListChemicalOrderController::class);
    // หน้า Profile user
    Route::get('/profile', [UserProfileController::class, 'index'])->name('profile');
    Route::get('/profile/edit', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [UserProfileController::class, 'update'])->name('profile.update');
    Route::delete('/users/{user}', [UsersController::class, 'destroy'])->name('users.destroy');
    // หน้า list chemicalorder
    Route::put('/chemicalorder/{id}', [EditListChemicalOrderController::class, 'update'])->name('chemicalorder.update');
    // Route::delete('/chemicalorder/{id}', [EditListChemicalOrderController::class, 'destroy'])->name('chemicalorder.delete');
    Route::delete('/chemicalorder/{id}', [ChemicalOrderController::class, 'destroy'])->name('chemicalorder.delete');

    // หน้าเพิ่ม chemical order
    Route::get('/chemicalorder/{orderId}/add-chemical', [AddChemicalOrderController::class, 'create'])->name('chemical.add');
    Route::post('/chemicalorder/add-chemical', [AddChemicalOrderController::class, 'store'])->name('chemical.store');

    // Route สำหรับดึงข้อมูล weight (ผ่าน controller ใหม่)
    Route::get('/get-data', [SerialDataController::class, 'getData'])->name('serial-data.get');
});

// จำกัดให้เฉพาะ Admin เท่านั้นที่เข้าถึงหน้า users ได้
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UsersController::class);
});

// หน้า Register
Route::get('/register', [AuthController::class, 'registerindex'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// หน้า login
Route::get('/login', [AuthController::class, 'loginindex'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// ออกจากระบบ
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::post('/chemical-order/upload', [ListChemicalOrderController::class, 'importExcelData'])
        ->name('chemical-order.upload');

    Route::post('/check-barcode', [ChemicalOrderController::class, 'checkBarcode']);

    Route::post('/api/chemical-order', [ChemicalOrderController::class, 'getChemicalOrder']);

    Route::post('/chemical-order/confirm/{id}', [ChemicalOrderController::class, 'confirmChemical'])
        ->name('chemicalorder.confirm');

    Route::post('/check-chemical', [ChemicalOrderController::class, 'checkChemical']);

    Route::get('/chemical-data/{orderNumber}', [ChemicalOrderController::class, 'getChemicalData']);


    Route::post('/check-employee', function (Request $request) {
        $employeeId = $request->input('employeeId');

        // ตรวจสอบในฐานข้อมูล
        $exists = User::where('employee_id', $employeeId)->exists();

        return response()->json(['exists' => $exists]);
    });

    Route::post('/save-prepared-by', function (Request $request) {
        $employeeId = $request->input('employeeId');
        $orderNumber = $request->input('orderNumber');

        // 🔎 ค้นหาชื่อพนักงานจากตาราง users
        $employee = User::where('employee_id', $employeeId)->first();

        if (!$employee) {
            return response()->json(['error' => 'ไม่พบพนักงานในระบบ'], 404);
        }

        // 🔎 ค้นหาข้อมูล chemical_orders จาก order_number
        $order = ChemicalOrder::where('order_number', $orderNumber)->first();

        if (!$order) {
            return response()->json(['error' => 'ไม่พบคำสั่งสารเคมีในระบบ'], 404);
        }

        // ✅ บันทึกชื่อพนักงานลงใน prepared_by
        $order->prepared_by = $employee->name;
        $order->save();

        return response()->json([
            'success' => true,
            'employeeName' => $employee->name
        ]);
    });
});
