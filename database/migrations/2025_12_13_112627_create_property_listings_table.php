<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('agency_id')->nullable()->constrained('agencies')->nullOnDelete();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('property_type')->nullable();
            $table->integer('rooms')->nullable();
            $table->integer('area')->nullable();
            $table->integer('floor')->nullable();
            $table->integer('total_floors')->nullable();
            $table->enum('repair_status', ['repaired','not_repaired','under_repair'])->default('repaired');
            $table->decimal('price', 12, 2)->nullable();
            $table->enum('price_type', ['monthly','daily','total'])->default('monthly');
            $table->string('city')->nullable();
            $table->string('region')->nullable();
            $table->string('address')->nullable();
            $table->string('metro')->nullable();
            $table->boolean('has_furniture')->default(false);
            $table->boolean('has_internet')->default(false);
            $table->boolean('has_heating')->default(false);
            $table->boolean('has_conditioner')->default(false);
            $table->boolean('has_parking')->default(false);
            $table->json('images')->nullable();
            $table->string('contact_phone')->nullable();
            $table->enum('status', ['active','inactive','pending'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_listings');
    }
};
