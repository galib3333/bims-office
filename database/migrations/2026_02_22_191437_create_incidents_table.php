<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();

            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);

            // 1–5 scale
            $table->unsignedTinyInteger('severity')->default(1);

            $table->string('category');
            $table->string('division')->nullable();
            $table->string('district')->nullable();
            $table->timestamp('occurred_at')->nullable();

            $table->timestamps();

            // Indexes
            $table->index(['latitude', 'longitude']);
            $table->index('severity');
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
