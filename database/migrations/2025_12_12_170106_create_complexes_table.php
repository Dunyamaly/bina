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
        Schema::create('complexes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');

            $table->string('name');
            $table->text('description')->nullable();
            $table->string('address')->nullable();

            $table->string('mobile1')->nullable();
            $table->string('mobile2')->nullable();
            $table->string('mobile3')->nullable();

            $table->text('credit_conditions')->nullable();

            $table->integer('block_count')->nullable();
            $table->integer('floor_count')->nullable();

            $table->text('iframe')->nullable();

            $table->integer('starting_price')->nullable();
            $table->integer('starting_area')->nullable();

            $table->string('delivery_status')->nullable();
            $table->string('builder')->nullable();
            $table->json('features')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complexes');
    }
};
