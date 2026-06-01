<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
            $table->foreignId('spare_id')->constrained('spares')->restrictOnDelete();
            $table->unsignedInteger('quantity_requested');
            $table->unsignedInteger('quantity_approved')->nullable();
            $table->unsignedInteger('quantity_dispatched')->nullable();
            $table->unsignedInteger('quantity_received')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamps();

            $table->unique(['request_id', 'spare_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('request_items');
    }
};
