<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UsersController extends Controller
{
    public function index()
    {
        $users = User::paginate(10);
        return view('home.pages.users.users', compact('users'));
    }

    public function create()
    {
        return view('home.pages.users.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'nullable|email|max:255|unique:users',
            'employee_id' => 'required|string|max:255|unique:users',
            'role' => 'required|string|in:admin,user',
            'password' => 'required|string|min:8|confirmed',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // ✅ เพิ่มตรวจสอบไฟล์ภาพ
        ]);

        $validatedData['password'] = bcrypt($validatedData['password']);

        // อัปโหลดรูปโปรไฟล์ ถ้ามีการแนบไฟล์มา
        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')->store('profile_pictures', 'public');
            $validatedData['profile_image'] = $imagePath;
        }

        User::create($validatedData);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('home.pages.users.edituser', compact('user'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'username' => 'required|string|max:255',
        'employee_id' => 'required|string|max:50',
        'role' => 'required|string|max:50',
        'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // ตรวจสอบรูปภาพ
    ]);

    // ค้นหาผู้ใช้ตาม id
    $user = User::findOrFail($id);

    // อัปเดตข้อมูลผู้ใช้
    $user->name = $request->input('name');
    $user->username = $request->input('username');
    $user->employee_id = $request->input('employee_id');
    $user->role = $request->input('role');

    // อัปโหลดรูปโปรไฟล์ ถ้ามีการแนบไฟล์มา
    if ($request->hasFile('profile_image')) {
        // ✅ ลบไฟล์เดิมก่อน
        if ($user->profile_image) {
            Storage::delete('public/' . $user->profile_image); // ลบไฟล์เดิม
        }

        // ✅ อัปโหลดไฟล์ใหม่
        $imagePath = $request->file('profile_image')->store('imgs/profiles', 'public');
        $user->profile_image = $imagePath; // เก็บชื่อไฟล์ในฐานข้อมูล
    }

    // บันทึกการเปลี่ยนแปลง
    $user->save();

    // รีไดเร็กต์กลับไปยังหน้า user list หรือที่คุณต้องการ
    return redirect()->route('users.index')->with('success', 'User updated successfully');
}


public function destroy(User $user)
{
        // ลบไฟล์โปรไฟล์ถ้ามี
    if ($user->profile_image) {
        Storage::delete('public/' . $user->profile_image);
    }

    // ลบข้อมูลผู้ใช้
    $user->delete();

    return redirect()->route('users.index')->with('success', 'User deleted successfully');
}


}
