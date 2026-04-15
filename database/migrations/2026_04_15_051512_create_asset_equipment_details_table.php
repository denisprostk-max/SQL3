<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_equipment_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('asset_id')->unique()->constrained('assets')->cascadeOnDelete();

            $table->string('model')->nullable();
            $table->text('specification')->nullable();
            $table->text('purpose')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('country')->nullable();
            $table->text('nr_info')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_equipment_details');
    }
};
