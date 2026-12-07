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
        Schema::create('printers', function (Blueprint $table) {
             $table->id();
            $table->string('brand', 100);
            $table->string('model', 100);
            $table->string('serial_number', 100)->unique();
            $table->enum('status', ['occupied', 'in_stock'])->default('in_stock');
            $table->enum('condition_status', ['working', 'broken'])->default('working');
            $table->string('office', 50)->nullable();
            $table->integer('workplace_number')->nullable();
            $table->timestamps();
    
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('printers');
    }
};
