<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('owner_user_id')->constrained('users');
            $table->boolean('is_active')->default(true);
            $table->decimal('commission_value', 8, 2)->default(0);
            $table->enum('commission_type', ['percentage', 'fixed'])->default('percentage');
            $table->string('slug')->unique();
            $table->string('payment_info')->default('transfer');
            $table->text('description')->nullable();
            $table->text('logo')->nullable();
            $table->string('cover_image')->nullable();
            $table->timestamps();
        });

    }


    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};
