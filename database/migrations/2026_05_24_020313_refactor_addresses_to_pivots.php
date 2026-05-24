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
        Schema::table('addresses', function (Blueprint $table) {
            $table->dropColumn(['client_id', 'number', 'complement']);
            $table->renameColumn('district', 'neighborhood');
        });

        Schema::create('addresses_clients', function (Blueprint $table) {
            $table->foreignId('address_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->string('number');
            $table->string('complement')->nullable();
            $table->timestamps();
            $table->primary(['address_id', 'client_id']);
        });

        Schema::create('addresses_suppliers', function (Blueprint $table) {
            $table->foreignId('address_id')->constrained()->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained()->cascadeOnDelete();
            $table->string('number');
            $table->string('complement')->nullable();
            $table->timestamps();
            $table->primary(['address_id', 'supplier_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses_suppliers');
        Schema::dropIfExists('addresses_clients');

        Schema::table('addresses', function (Blueprint $table) {
            $table->renameColumn('neighborhood', 'district');
            $table->foreignId('client_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('number')->nullable();
            $table->string('complement')->nullable();
        });
    }
};
