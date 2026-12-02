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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('phone');
        $table->string('address');
        $table->string('city')->nullable();
        $table->string('preferred_date')->nullable();
        $table->string('preferred_time')->nullable();
        $table->string('payment_method');
        $table->decimal('total', 10, 2);
        $table->json('items');
        $table->string('status')->default('pendiente');
        $table->integer('tryton_sale_id')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
