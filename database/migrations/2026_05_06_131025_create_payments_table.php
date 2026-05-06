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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->string('provider');
            $table->string('external_id')->nullable()->index();
            $table->string('order_id')->index();

            $table->decimal('amount', 12, 2);
            $table->string('currency', 3);
            $table->string('description')->nullable();

            $table->string('status')->index();
            $table->string('payment_url')->nullable();

            $table->json('raw_response')->nullable();

            $table->timestamps();

            $table->unique(['provider', 'order_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
