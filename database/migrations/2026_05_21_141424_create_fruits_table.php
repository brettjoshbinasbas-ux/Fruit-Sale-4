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
        Schema::create('fruits', function (Blueprint $table) {
            $table->id();
            $table->string('fruit_name');
            $table->enum('category',['citrus','berry'])->default('citrus');
            $table->decimal('price_per_kilogram',10,2)->default(0.00);
            $table->integer('stock_quantity')->default(0);
            $table->text('description')->nullable();
            $table->enum('availability',['available','unavailable'])->default('available');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fruits');
    }
};
