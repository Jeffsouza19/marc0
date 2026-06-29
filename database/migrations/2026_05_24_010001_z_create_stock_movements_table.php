<?php

declare(strict_types = 1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('stock_movement_type_id')->constrained()->onDelete('restrict');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('sale_id')->nullable()->constrained()->onDelete('set null');
            $table->unsignedInteger('quantity');        // positive = IN, negative = OUT
            $table->unsignedInteger('balance_before'); // stock snapshot before this movement
            $table->unsignedInteger('balance_after');   // stock snapshot after this movement
            $table->string('reference_type')->nullable(); // e.g. 'App\Models\Purchase', 'App\Models\Sale'
            $table->unsignedBigInteger('reference_id')->nullable(); // polymorphic FK
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();

            // Indexes
            $table->index(['product_id', 'created_at']);
            $table->index(['tenant_id', 'created_at']);
            $table->index('reference_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
