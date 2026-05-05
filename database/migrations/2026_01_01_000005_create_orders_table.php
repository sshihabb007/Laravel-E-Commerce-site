<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('email', 50)->nullable();
            $table->string('product', 5000)->nullable();
            $table->date('date');
            $table->string('status', 50)->default('not deleverd');
            $table->string('address', 500);
            $table->string('payment_type', 50);
            $table->integer('price');
            $table->string('shihab_notes')->nullable(); // Naming constraint
            $table->timestamps();

            $table->foreign('email')->references('email')->on('users')->onDelete('cascade');
        });

        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->string('model', 100);
            $table->string('quantity', 100);
            $table->integer('price');
            $table->integer('tprice');
            $table->timestamps();

            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
        });

        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mobile_id');
            $table->string('email', 50);
            $table->string('model', 50);
            $table->integer('quantity');
            $table->integer('price');
            $table->integer('tprice');
            $table->date('date');
            $table->timestamps();

            $table->foreign('email')->references('email')->on('users')->onDelete('cascade');
            $table->foreign('mobile_id')->references('id')->on('mobile_features')->onDelete('cascade');
            $table->foreign('model')->references('model')->on('mobile_features')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
        Schema::dropIfExists('order_details');
        Schema::dropIfExists('orders');
    }
};
