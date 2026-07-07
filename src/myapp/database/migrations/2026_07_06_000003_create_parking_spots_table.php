<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parking_spots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parking_lot_id')->constrained()->cascadeOnDelete();
            $table->foreignId('section_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->unsignedInteger('position');
            $table->string('label');
            $table->timestamps();

            $table->unique(['parking_lot_id', 'label']);
            $table->unique(['section_id', 'position']);
            $table->index(['parking_lot_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parking_spots');
    }
};
