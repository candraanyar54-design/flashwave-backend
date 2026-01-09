<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            $table->string('invoice');
            $table->unsignedBigInteger('customer_id');

            $table->string('courier');
            $table->string('service');
            $table->bigInteger('cost_courier');
            $table->integer('weight');

            $table->string('name');
            $table->string('phone');

            // ✅ FINAL: optional
            $table->string('province')->nullable();
            $table->string('city')->nullable();

            $table->text('address');

            $table->bigInteger('grand_total');

            $table->enum('status', [
                'pending',
                'success',
                'failed',
                'expired'
            ])->default('pending');

            $table->string('snap_token')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
