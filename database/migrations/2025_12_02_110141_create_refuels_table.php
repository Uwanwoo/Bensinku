<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('refuels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fuel_type_id')->constrained()->cascadeOnDelete();

            $table->string('spbu'); // disimpan juga di sini biar cepat filter
            $table->date('filled_at');
            $table->unsignedInteger('odometer')->nullable();

            $table->decimal('price_per_liter', 10, 2);
            $table->decimal('liters', 10, 2);
            $table->decimal('total_price', 12, 2);

            $table->string('receipt_path')->nullable();
            $table->longText('ocr_text')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refuels');
    }
};
