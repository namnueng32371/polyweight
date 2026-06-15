<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('chemical_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // code ถังสารเคมี
            $table->string('chemical_name');         // ชื่อสารเคมี
            $table->integer('quantity');             // จำนวน
            $table->time('plan_time')->nullable();   // Plan Time
            $table->time('plan_start')->nullable();   // Plan Time
            $table->date('order_date')->nullable();   // ประจำวันที่
            $table->string('prepared_by')->nullable(); // ชื่อผู้เตรียม
            $table->string('confirm_chemical')->nullable();         // ยืนยันสารเคมี
            $table->string('status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chemical_orders');
    }
};
