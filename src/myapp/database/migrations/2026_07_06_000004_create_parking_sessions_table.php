<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parking_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parking_lot_id')->constrained()->cascadeOnDelete();
            $table->string('licence_plate');
            $table->string('vehicle_type');
            $table->timestamp('parked_at');
            $table->timestamp('unparked_at')->nullable();
            $table->timestamps();

            $table->index(['parking_lot_id', 'licence_plate']);
        });

        DB::statement(
            'CREATE UNIQUE INDEX parking_sessions_active_plate_unique
             ON parking_sessions (parking_lot_id, licence_plate)
             WHERE unparked_at IS NULL'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('parking_sessions');
    }
};
