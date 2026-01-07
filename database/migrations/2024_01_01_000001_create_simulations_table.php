<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simulations', function (Blueprint $table) {
            $table->id();
            $table->decimal('daily_savings', 15, 2);
            $table->decimal('weekly_result', 15, 2);
            $table->decimal('monthly_result', 15, 2);
            $table->decimal('semester_result', 15, 2);
            $table->decimal('yearly_result', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simulations');
    }
};
