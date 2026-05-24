<?php

declare(strict_types = 1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration
{
    public function up(): void
    {
        Schema::create('installments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('sale_id')->constrained('sales')->cascadeOnDelete();
            $table->foreignId('status_id')->constrained('installment_statuses')->cascadeOnDelete();
            $table->foreignId('original_installment_id')->nullable()->constrained('installments')->nullOnDelete();
            $table->integer('amount'); // in cents
            $table->date('due_date');
            $table->dateTime('paid_at')->nullable();
            $table->string('asaas_payment_id')->nullable();
            $table->string('asaas_payment_link')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('installments');
    }
};
