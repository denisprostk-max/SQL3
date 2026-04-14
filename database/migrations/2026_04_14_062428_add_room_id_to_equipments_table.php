<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipments', function (Blueprint $table) {
            if (Schema::hasColumn('equipments', 'location_id')) {
                $table->dropConstrainedForeignId('location_id');
            }

            $table->foreignId('room_id')->nullable()->after('material_responsible_person_id')
                ->constrained('rooms')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('equipments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('room_id');

            $table->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
        });
    }
};
