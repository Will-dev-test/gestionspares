<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spare_id')->constrained('spares')->restrictOnDelete();
            $table->foreignId('location_id')->constrained('locations')->restrictOnDelete();
            $table->string('serial_number')->nullable();
            $table->enum('condition', ['new', 'repaired', 'reused'])->nullable();
            $table->unsignedInteger('quantity_new')->nullable();
            $table->unsignedInteger('quantity_repaired')->nullable();
            $table->unsignedInteger('quantity_reused')->nullable();
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->index(['spare_id', 'location_id']);
            $table->unique(['spare_id', 'location_id', 'serial_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock');
    }
};
