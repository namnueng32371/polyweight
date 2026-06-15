<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * กำหนดค่าที่สามารถบันทึกลงฐานข้อมูลได้
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'employee_id', // รหัสพนักงาน
        'name',        // ชื่อ-นามสกุล
        'username',    // ชื่อผู้ใช้
        'email',       // อีเมล (nullable)
        'password',    // รหัสผ่าน
        'role',        // บทบาท
    ];

    /**
     * กำหนดค่าที่ต้องซ่อนไม่ให้ถูกแสดงผล
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * กำหนดค่าที่ต้องแปลงข้อมูล
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * กำหนดให้ระบบใช้ `username` แทน `email` สำหรับการล็อกอิน
     */
    public function getAuthIdentifierName()
    {
        return 'username';
    }
}
