<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserProfileController extends Controller
{
    // ฟังก์ชันสำหรับแสดงหน้าโปรไฟล์
    public function index()
    {
        return view('home.pages.users.profile');  // ปรับเป็น view ที่คุณต้องการแสดงผล
    }

    // แสดงฟอร์มแก้ไขโปรไฟล์
    public function edit()
    {
        return view('profile.edit'); // ให้ไปที่ view profile.edit
    }

    // อัพเดตโปรไฟล์
    public function update(Request $request)
    {
        // การตรวจสอบข้อมูล
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . Auth::id(),
            // ถ้ามีฟิลด์อื่นๆ เช่น รูปโปรไฟล์ ก็สามารถเพิ่ม validation ที่นี่
        ]);

        // อัพเดตข้อมูลในฐานข้อมูล
        $user = Auth::user();
        $user->name = $request->input('name');
        $user->email = $request->input('email');

        // ถ้ามีการอัพโหลดรูปโปรไฟล์
        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $user->profile_picture = $path;
        }

        $user->save();

        return redirect()->route('profile')->with('success', 'Profile updated successfully.');
    }
}
