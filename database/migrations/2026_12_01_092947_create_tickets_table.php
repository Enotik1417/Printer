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
        Schema::create('tickets', function (Blueprint $table) {
                 $table->id();
            $table->foreignId('applicant_id')->constrained('employees');
            $table->foreignId('specialist_id')->nullable()->constrained('employees');
            $table->foreignId('printer_id')->constrained('printers');
            $table->foreignId('installed_cartridge_id')->nullable()->constrained('cartridges');
            $table->foreignId('removed_cartridge_id')->nullable()->constrained('cartridges');
            $table->dateTime('broken_at');
            $table->dateTime('closed_at')->nullable();
            $table->text('problem_description');
            $table->text('work_done')->nullable();
            $table->enum('status', ['new', 'in_progress', 'completed'])->default('new');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
