<?php

declare(strict_types = 1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('slug');
            $table->string('brand');
            $table->decimal('purchase_price', 10, 2);
            $table->decimal('suggested_sale_price', 10, 2);
            $table->foreignId('measurement_unit_id')->constrained('measurement_units');
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->decimal('min_stock', 10, 3)->default(0);
            $table->decimal('current_stock', 10, 3)->default(0);
            $table->decimal('total_value', 12, 2)->default(0)->comment('Consolidated: current_stock * purchase_price');
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['tenant_id', 'slug', 'brand', 'supplier_id'], 'products_unique_catalog');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
