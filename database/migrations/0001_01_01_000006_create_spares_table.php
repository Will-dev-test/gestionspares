<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spares', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 50);
            $table->string('spare_name', 100);
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->boolean('has_serial')->default(false);
            $table->string('unit', 20)->default('piece');
            $table->text('description')->nullable();
            $table->unsignedInteger('min_quantity')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('reference');
            $table->index('category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spares');
    }
};
