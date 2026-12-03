<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0632_record', function (Blueprint $table) {
            $table->id();
            $table->string('quote_no');
            $table->string('prospect_name');
            $table->unsignedInteger('margin_pct')->default(0);
            $table->decimal('fee_amount', 12, 2)->default(0);
            $table->string('reference_code');
            $table->string('priority_band');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0632_record');
    }
};
