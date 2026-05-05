<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mobile_features', function (Blueprint $table) {
            $table->id();
            $table->string('image', 1000)->nullable();
            $table->string('model', 50)->unique();
            $table->string('brand', 50);
            $table->string('dimensions', 100)->nullable();
            $table->string('weight', 50)->nullable();
            $table->string('body_build', 100)->nullable();
            $table->string('sim', 50)->nullable();
            $table->string('technology', 50)->nullable();
            $table->string('display_type', 100)->nullable();
            $table->string('display_size', 100)->nullable();
            $table->string('display_protection', 100)->nullable();
            $table->string('multitouch', 100)->nullable();
            $table->string('os', 100)->nullable();
            $table->string('chipset', 100)->nullable();
            $table->string('cpu', 100)->nullable();
            $table->string('gpu', 100)->nullable();
            $table->string('card_slot', 50)->nullable();
            $table->string('internal_memory', 100)->nullable();
            $table->string('primary_camera', 100)->nullable();
            $table->string('camera_feature', 100)->nullable();
            $table->string('video_quality', 50)->nullable();
            $table->string('secondary_camera', 100)->nullable();
            $table->string('alert', 50)->nullable();
            $table->string('loudspeaker', 50)->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('sold_quantity')->default(0);
            $table->integer('price')->default(0);
            $table->string('sshihabb007_meta')->nullable(); // Naming constraint
            $table->timestamps();

            $table->foreign('brand')->references('brand_name')->on('brands')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobile_features');
    }
};
