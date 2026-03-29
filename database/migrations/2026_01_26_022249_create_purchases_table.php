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
        Schema::disableForeignKeyConstraints();

        Schema::create('purchases', function (Blueprint $table) {
        $table->id();
        $table->foreignId('id_user')->nullable()->constrained('user')->onDelete('set null');
        $table->foreignId('id_client')->nullable()->constrained('client')->onDelete('set null');
        $table->date('purchase_date')->nullable();
        // Es mejor permitir que sean 0 por defecto para evitar errores al insertar
        $table->decimal('total_items', 12, 2)->default(0);
        $table->decimal('total_expenses', 12, 2)->default(0);
        $table->decimal('total_final', 12, 2)->default(0);
        $table->decimal('amount_deposited', 12, 2)->default(0);
        
        $table->integer('status')->default(1);
        $table->timestamps(); 
    });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
