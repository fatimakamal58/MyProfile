<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('portfolio_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolioId')->constrained('portfolios')->onDelete('cascade');
            $table->string('titel');
            $table->string('type');
            $table->string('portfolioImage');
            $table->text('description');
            $table->string('link');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolio_contents');
    }
};
