<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_software_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('asset_id')->unique()->constrained('assets')->cascadeOnDelete();

            $table->string('version')->nullable();
            $table->text('software_specification')->nullable();
            $table->string('operating_system')->nullable();
            $table->text('purpose')->nullable();
            $table->string('developer_country')->nullable();
            $table->text('nr_info')->nullable();
            $table->date('license_expiry_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_software_details');
    }
};
