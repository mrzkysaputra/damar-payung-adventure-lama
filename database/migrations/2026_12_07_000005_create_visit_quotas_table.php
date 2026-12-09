<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visit_quotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curug_id')->constrained()->cascadeOnDelete(); // komposisi
            $table->date('date');
            $table->unsignedInteger('max_quota');
            $table->unsignedInteger('used')->default(0);
            $table->unique(['curug_id', 'date']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visit_quotas');
    }
};
