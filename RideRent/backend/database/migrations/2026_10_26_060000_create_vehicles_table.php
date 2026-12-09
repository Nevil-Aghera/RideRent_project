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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('brand');
            $table->enum('type', ['car', 'bike']);
            $table->string('city');
            $table->decimal('price_per_hour', 10, 2);
            $table->integer('km_per_hour_included');
            $table->integer('seats');
            $table->enum('fuel_type', ['Petrol', 'Diesel', 'Electric']);
            $table->enum('transmission', ['Auto', 'Manual']);
            $table->text('image_url');
            $table->text('description')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('available')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
