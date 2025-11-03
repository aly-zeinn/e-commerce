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
        Schema::create('featured_offers', function (Blueprint $table) {
            $table->id();
            $table->string('position'); // featured1 (large left), featured2 (small top right), featured3 (small bottom right)
            $table->string('image');
            $table->string('title')->nullable();
            $table->string('old_price')->nullable();
            $table->string('new_price')->nullable();
            $table->string('link')->nullable();
            $table->string('countdown_date')->nullable();
            $table->text('features')->nullable(); // JSON for features list
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('featured_offers');
    }
};
