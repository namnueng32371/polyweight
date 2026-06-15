<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('serial_port_data', function (Blueprint $table) {
            $table->id();
            $table->decimal('weight', 8, 2);
            $table->decimal('min', 8, 2);
            $table->decimal('max', 8, 2);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('serial_port_data');
    }
};
