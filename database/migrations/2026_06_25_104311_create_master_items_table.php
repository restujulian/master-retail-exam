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
        Schema::create('master_items', function (Blueprint $table) {
            $table->id(); // For Indexing
            $table->string('item_code', 64);
            $table->string('item_name', 256);
            $table->string('brand', 128);
            $table->string('category', 128);
            $table->string('sub_category', 128);
            $table->string('size', 64);
            $table->string('color', 128);
            $table->string('season', 128);
            $table->tinyInteger('active')->default(1)->comment('0=false 1=true');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_items');
    }
};
