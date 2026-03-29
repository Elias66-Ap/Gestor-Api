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

        Schema::create('purchases_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('purchases')->onDelete('cascade');
            $table->string('name_fruit', 400);
            $table->integer('planned_boxes');
            $table->decimal('planned_price', 10, 2);
            $table->decimal('planned_weight', 10, 2);
            $table->integer('final_boxes')->nullable();
            $table->decimal('final_price', 10, 2)->nullable();
            $table->decimal('final_weight', 10, 2)->nullable();
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->integer('paid')->default(0);

            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases_items');
    }
};
