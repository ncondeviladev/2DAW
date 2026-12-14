<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('labels', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();

            $table->string('product');
            $table->string('variety')->nullable();
            $table->unsignedInteger('net_weight_g');
            $table->string('caliber')->nullable();
            $table->string('origin');
            $table->string('batch');
            $table->string('packer');
            $table->string('product_code');
            $table->string('barcode', length: 13);
            $table->date('packaged_at');

            $table->text('description');
            $table->string('photo_path')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('labels');
    }
};