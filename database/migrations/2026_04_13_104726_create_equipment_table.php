<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipments', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('model')->nullable();
            $table->text('specification')->nullable();
            $table->text('purpose')->nullable();

            $table->foreignId('manufacturer_id')->nullable()->constrained()->nullOnDelete();

            $table->string('responsible_person')->nullable();
            $table->foreignId('material_responsible_person_id')->nullable()->constrained('people')->nullOnDelete();

            $table->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('technical_state_id')->nullable()->constrained()->nullOnDelete();

            $table->string('serial_number')->nullable();
            $table->string('inventory_number')->unique();
            $table->decimal('purchase_price', 15, 2)->nullable();
            $table->date('purchase_date')->nullable();
            $table->string('certification')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipments');
    }
};
