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
        
Schema::create('aircraft', function (Blueprint $table) {
    $table->id('aircraft_id');
    $table->string('name');
    $table->enum('type', ['Private', 'Commercial', 'Helicopter']);
    $table->year('year');
    $table->integer('hours_flown');
    $table->decimal('price', 15, 2);
    $table->string('location');
    $table->string('image_url')->nullable();
    $table->foreignId('seller_id')->constrained('users', 'id'); // Anggap seller adalah user
    $table->foreignId('jenis_id')->constrained('jenis', 'jenis_id');
    $table->softDeletes(); // Untuk fitur soft delete
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aircraft');
    }
};
