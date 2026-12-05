<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eredmeny', function (Blueprint $table) {
            $table->id();
            $table->date('datum');
            $table->foreign('datum')->references('datum')->on('gp')->cascadeOnDelete();
            $table->foreignId('pilotaaz')->constrained('pilota', 'az')->cascadeOnDelete();
            $table->unsignedTinyInteger('helyezes')->nullable();
            $table->string('hiba', 30)->nullable();
            $table->string('csapat', 40)->nullable();
            $table->string('tipus', 30);
            $table->string('motor', 30);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eredmeny');
    }
};
