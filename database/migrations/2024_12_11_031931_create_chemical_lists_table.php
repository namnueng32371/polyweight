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
        Schema::create('chemical_lists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chemical_order_id')
                ->constrained('chemical_orders') // เชื่อมกับตาราง chemical_orders
                ->onDelete('cascade');
            $table->string('code');   // Code
            $table->string('cln');    // CLN
            $table->string('channel'); // Channel
            $table->integer('batch');  // Batch
            $table->float('min');     // Min
            $table->float('mean');    // Mean
            $table->float('max');     // Max
            $table->time('std_time')->nullable(); // Std Time
            $table->time('start')->nullable();   // Start
            $table->time('end')->nullable();     // End
            $table->time('actual_start')->nullable(); // Actual Start
            $table->time('actual_end')->nullable();   // Actual End
            $table->float('performance')->nullable(); // Performance
            $table->string('status')->nullable(); // Status
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chemical_lists');
    }
};
