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
        Schema::create('education', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resumId')->constrained('resums')->onDelete('cascade');
            $table->string('universityName')->nullable();
            $table->string('collageName')->nullable();
            $table->string('degree')->nullable();
            $table->string('description')->nullable();
            $table->date('form')->nullable();
            $table->date('to')->nullable();
            $table->boolean('upToNow')->nullable()->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('education');
    }
};
