<?php

declare(strict_types = 1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movement_types', function (Blueprint $table): void {
            $table->id();
            $table->string('name');           // IN | purchase | adjustment | OUT | sale | scrap
            $table->string('description')->nullable();
            $table->string('color')->default('#6B7280'); // Hex color for UI
            $table->string('entry_type');     // IN | OUT — direction of movement
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movement_types');
    }
};
