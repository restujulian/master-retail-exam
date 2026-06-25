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
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->string('warehouse_code', 64);
            $table->string('item_code', 64);
            $table->integer('quantity')->default(0);
            $table->string('measurement', 64)->default('Pcs');
            $table->enum('type', ['in', 'out']);
            $table->text('remarks')->nullable();
            $table->string('user_update');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
