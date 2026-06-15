<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Middleware\RoleMiddleware;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function loginindex()
    {
        return view('home.pages.auth.login');
    }

    // แสดงหน้า Register
    public function registerindex()
    {
        return view('home.pages.auth.register');
    }



    // ประมวลผล Register
    public function register(Request $request)
    {
        // ตรวจสอบค่าที่รับมา
        $request->validate([
            'employee_id' => 'required|unique:users', // ตรวจสอบรหัสพนักงาน
            'name' => 'required|string',
            'username' => 'required|unique:users', // ตรวจสอบ username
            'email' => 'nullable|email|unique:users', // ตรวจสอบ email (ถ้ามี)
            'password' => 'required|confirmed|min:8'
        ]);

        // สร้างผู้ใช้ใหม่
        User::create([
            'employee_id' => $request->employee_id,
            'name' => $request->name,
            'username' => $request->username, // ใช้ username แทน email
            'email' => $request->email, // ใส่ค่า email (ถ้ามี)
            'password' => Hash::make($request->password), // เข้ารหัสรหัสผ่าน
        ]);

        return redirect()->route('login')->with('success', 'สมัครสมาชิกสำเร็จ');
    }

    // ตรวจสอบข้อมูลล็อกอิน
    public function login(Request $request)
{
    $credentials = $request->validate([
        'username' => ['required'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return redirect()->intended('dashboard');
    }

    // เพิ่ม error message ใน session
    return back()->withErrors(['auth' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง กรุณาลองใหม่อีกครั้ง']);
}


    // ออกจากระบบ
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login'); // เปลี่ยนเส้นทางไปหน้า Login
    }
}
