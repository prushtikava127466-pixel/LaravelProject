<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calibration_records', function (Blueprint $table): void {
            $table->id();
            $table->string('equipment_name', 150);
            $table->string('asset_number', 80)->unique();
            $table->string('department', 120);
            $table->date('last_calibration_date');
            $table->date('next_due_date')->index();
            $table->string('calibration_result', 40);
            $table->string('responsible_technician', 150);
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calibration_records');
    }
};
