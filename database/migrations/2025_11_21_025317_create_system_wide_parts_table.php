<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('system_wide_parts', function (Blueprint $table) {
            $table->id();
            $table->string('active');
            $table->string('part_type');
            $table->string('manufacturer');
            $table->string('model_number');
            $table->decimal('list_price')->nullable();
            $table->timestamps();

            $table->unique(['manufacturer', 'model_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_wide_parts');
    }
};
