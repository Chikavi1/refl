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
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained();
            $table->foreignId('affiliate_id')->nullable()->constrained();
            $table->string('external_id')->unique(); // stripe_payment_id
            $table->decimal('amount', 10, 2); // total compra
            $table->decimal('commission_amount', 10, 2);
            $table->enum('status', ['pending', 'approved', 'refunded'])->default('pending');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
