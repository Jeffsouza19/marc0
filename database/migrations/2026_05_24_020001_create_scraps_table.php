<?php

declare(strict_types = 1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration
{
    public function up(): void
    {
        Schema::create('scraps', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');

            // Origin tracking
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('sale_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('project_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('scrap_status_id')->nullable()->constrained()->onDelete('set null');

            // Physical dimensions (retalhos de mármore/granito)
            $table->decimal('width', 8, 2)->nullable()->comment('cm');
            $table->decimal('height', 8, 2)->nullable()->comment('cm');
            $table->decimal('area', 10, 4)->nullable()->comment('m² — computed: width * height / 10000');
            $table->decimal('thickness', 5, 2)->nullable()->comment('cm — espessura da placa');

            // Stock & pricing
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_cost', 10, 2)->nullable()->comment('custo por unidadepor metro quadrado');
            $table->decimal('sale_price', 10, 2)->nullable()->comment('preço de venda sugerido');

            // Material identification
            $table->string('material_description')->nullable()->comment('ex: Mármore Carrara Branco');
            $table->text('notes')->nullable();
            $table->timestamp('discarded_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['tenant_id', 'scrap_status_id']);
            $table->index(['product_id', 'area']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scraps');
    }
};
