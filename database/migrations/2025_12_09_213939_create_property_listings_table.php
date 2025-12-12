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
        Schema::create('property_listings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');

            $table->unsignedBigInteger('agency_id')->nullable();
            $table->foreign('agency_id')->references('id')->on('agencies')->onDelete('set null');

            // Basic info
            $table->string('title')->nullable();
            $table->text('description')->nullable();

            // Property details
            $table->string('property_type')->nullable(); // Admin enters manually
            $table->integer('rooms')->nullable();
            $table->integer('area')->nullable(); // m²
            $table->integer('floor')->nullable();
            $table->integer('total_floors')->nullable();

            // Condition
            $table->enum('repair_status', ['repaired', 'not_repaired', 'under_repair'])->default('repaired');

            // Pricing
            $table->decimal('price', 12, 2)->nullable();
            $table->enum('price_type', ['monthly', 'daily', 'total'])->default('monthly');

            // Location
            $table->string('city')->nullable();
            $table->string('region')->nullable();
            $table->string('address')->nullable();
            $table->string('metro')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Features
            $table->boolean('has_furniture')->default(false);
            $table->boolean('has_internet')->default(false);
            $table->boolean('has_heating')->default(false);
            $table->boolean('has_conditioner')->default(false);
            $table->boolean('has_parking')->default(false);

            // Images (JSON)
            $table->json('images')->nullable();

            // Contact
            $table->string('contact_phone')->nullable();

            // Status
            $table->enum('status', ['active', 'inactive', 'pending'])->default('active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_listings');
    }
};
