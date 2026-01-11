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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->enum('status', ['active', 'stock', 'unserviceable', 'expiring'])->default('stock');
            $table->integer('stock_quantity')->default(0);
            $table->date('acquisition_date')->nullable();
            $table->date('expiration_date')->nullable();
            $table->string('serial_number')->nullable();
            $table->softDeletes();
            $table->timestamps();

            // Indexes for performance
            $table->index('status');
            $table->index('expiration_date');
            $table->index('acquisition_date');
            $table->index('stock_quantity');
            $table->index('category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
