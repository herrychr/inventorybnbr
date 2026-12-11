<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('item_code', 50)->unique();
            $table->string('serial_number', 100)->nullable()->unique();
            $table->string('name', 150);
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('room_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('item_type', ['asset', 'consumable'])->default('asset');
            $table->integer('stock')->default(1);
            $table->integer('min_stock')->default(0);
            $table->string('unit', 30)->default('unit');
            $table->enum('item_condition', ['baik', 'rusak_ringan', 'rusak_berat', 'hilang'])->default('baik');
            $table->date('purchase_date')->nullable();
            $table->decimal('price', 15, 2)->default(0);
            $table->integer('useful_life_months')->default(0);
            $table->decimal('salvage_value', 15, 2)->default(0);
            $table->enum('depreciation_method', ['none', 'straight_line'])->default('none');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
