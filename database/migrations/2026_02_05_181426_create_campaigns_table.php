<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();

            // Relación
            $table->foreignId('business_id')
                ->constrained()
                ->cascadeOnDelete();

            // Identidad
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();

            // Estado
            $table->enum('status', ['draft', 'active', 'paused', 'ended'])
                ->default('draft');

            // Duración
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();

            // Conversión
            $table->enum('conversion_type', ['sale', 'subscription', 'lead'])
                ->default('sale');

            // Comisión
            $table->enum('commission_type', ['percentage', 'fixed'])
                ->default('percentage');

            $table->decimal('commission_value', 8, 2);

            $table->enum('commission_scope', [
                'first_payment',
                'recurring',
                'lifetime'
            ])->default('first_payment');

            $table->unsignedInteger('commission_duration_months')->nullable();

            // Tracking / atribución
            $table->unsignedInteger('cookie_duration_days')->default(30);

            $table->enum('attribution_model', [
                'first_click',
                'last_click'
            ])->default('last_click');

            // Acceso afiliados
            $table->boolean('approval_required')->default(false);
            $table->enum('visibility', ['public', 'private'])
                ->default('public');

            $table->timestamps();

            // Un slug único por negocio
            $table->unique(['business_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
