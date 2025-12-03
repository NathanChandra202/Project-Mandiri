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
        Schema::table('transactions', function (Blueprint $table) {
            // nambahin kolom price 
            $table->decimal('price', 15, 2)->after('status');

            // nambahin foreign key ke cara_bayar
            $table->foreignId('cara_bayar_id')->after('price')->constrained('cara_bayars', 'cara_bayar_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['cara_bayar_id']);
            $table->dropColumn('cara_bayar_id');
            $table->dropColumn('price');
        });
    }
};
